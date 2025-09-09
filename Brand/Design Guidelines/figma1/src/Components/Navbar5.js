import React from 'react'
import './Navbar5.css'
import ImgAsset from '../public'
import undefined from "./undefined"
export default function Navbar5 () {
	return (
		<div className='Navbar5_Navbar5'>
			<div className='Content'>
				<div className='Column'>
					<div className='logo'>
						<img className='Vector' src = {ImgAsset.Navbar5_Vector} />
						<img className='Vector_1' src = {ImgAsset.Navbar5_Vector_1} />
						<img className='Vector_2' src = {ImgAsset.Navbar5_Vector_2} />
						<img className='Vector_3' src = {ImgAsset.Navbar5_Vector_3} />
					</div>
					<div className='Column_1'>
						<span className='LinkOne'>Link One</span>
						<span className='LinkTwo'>Link Two</span>
						<span className='LinkThree'>Link Three</span>
						<div className='NavLinkDropdown'>
							<span className='LinkFour'>Link Four</span>
							<div className='ChevronDown'>
								<img className='Vector_4' src = {ImgAsset.Navbar5_Vector_4} />
							</div>
						</div>
					</div>
				</div>
				<div className='Column_2'>
					<undefined className='Button'/>
					<undefined className='Button_1'/>
				</div>
			</div>
			<div className='MegaMenu'>
				<div className='Menu'>
					<div className='MenuList'>
						<span className='Pagegroupone'>Page group one</span>
						<div className='MenuItem'>
							<undefined className='IconRelume'/>
							<div className='Content_1'>
								<span className='PageOne'>Page One</span>
								<span className='Loremipsumdolorsitametconsecteturelit'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_1'>
							<undefined className='IconRelume_1'/>
							<div className='Content_2'>
								<span className='PageTwo'>Page Two</span>
								<span className='Loremipsumdolorsitametconsecteturelit_1'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_2'>
							<undefined className='IconRelume_2'/>
							<div className='Content_3'>
								<span className='PageThree'>Page Three</span>
								<span className='Loremipsumdolorsitametconsecteturelit_2'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_3'>
							<undefined className='IconRelume_3'/>
							<div className='Content_4'>
								<span className='PageFour'>Page Four</span>
								<span className='Loremipsumdolorsitametconsecteturelit_3'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
					</div>
					<div className='MenuList_1'>
						<span className='Pagegrouptwo'>Page group two</span>
						<div className='MenuItem_4'>
							<undefined className='IconRelume_4'/>
							<div className='Content_5'>
								<span className='PageFive'>Page Five</span>
								<span className='Loremipsumdolorsitametconsecteturelit_4'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_5'>
							<undefined className='IconRelume_5'/>
							<div className='Content_6'>
								<span className='PageSix'>Page Six</span>
								<span className='Loremipsumdolorsitametconsecteturelit_5'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_6'>
							<undefined className='IconRelume_6'/>
							<div className='Content_7'>
								<span className='PageSeven'>Page Seven</span>
								<span className='Loremipsumdolorsitametconsecteturelit_6'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
						<div className='MenuItem_7'>
							<undefined className='IconRelume_7'/>
							<div className='Content_8'>
								<span className='PageEight'>Page Eight</span>
								<span className='Loremipsumdolorsitametconsecteturelit_7'>Lorem ipsum dolor sit amet consectetur elit</span>
							</div>
						</div>
					</div>
				</div>
				<div className='Blog'>
					<span className='FeaturedfromBlog'>Featured from Blog</span>
					<div className='BlogList'>
						<div className='BlogItem'>
							<img className='PlaceholderImage' src = {ImgAsset.Navbar5_PlaceholderImage} />
							<div className='Content_9'>
								<div className='Content_10'>
									<span className='ArticleTitle'>Article Title</span>
									<span className='Loremipsumdolorsitametconsecteturadipiscingelit'>Lorem ipsum dolor sit amet, consectetur adipiscing elit</span>
								</div>
								<span className='Readmore'>Read more</span>
							</div>
						</div>
						<div className='BlogItem_1'>
							<img className='PlaceholderImage_1' src = {ImgAsset.Navbar5_PlaceholderImage} />
							<div className='Content_11'>
								<div className='Content_12'>
									<span className='ArticleTitle_1'>Article Title</span>
									<span className='Loremipsumdolorsitametconsecteturadipiscingelit_1'>Lorem ipsum dolor sit amet, consectetur adipiscing elit</span>
								</div>
								<span className='Readmore_1'>Read more</span>
							</div>
						</div>
					</div>
					<undefined className='Button_2'/>
				</div>
			</div>
		</div>
	)
}